#!/usr/bin/env python3
"""Transform AdminLTE modals to Metronic Bootstrap 5 style (admin modules only)."""

import re
from pathlib import Path

BASE = Path(__file__).resolve().parent.parent / "resources/views/metronic_theme/backend"

ADMIN_MODULES = [
    "manajemen_permissions",
    "manajemen_roles",
    "manajemen_data_users",
    "manajemen_data_verifikators",
    "manajemen_data_administrators",
    "periode_penilaians",
    "pengumumans",
    "dosens",
]

SKIP_FILES = set()


def add_solid_to_controls(html: str) -> str:
  def repl(m):
    cls = m.group(1)
    if "form-control-solid" in cls or "form-select-solid" in cls:
      return m.group(0)
    if "form-select" in cls:
      return f'class="{cls} form-select-solid"'
    return f'class="{cls} form-control-solid"'

  return re.sub(r'class="(form-control[^"]*)"', repl, html)


def extract_title(html: str, is_edit: bool) -> str:
  m = re.search(r'Form\s+(?:Tambah|Edit)\s+([^<\n]+)', html, re.I)
  if m:
    title = m.group(1).strip()
    return ("Edit " if is_edit else "Tambah ") + title.replace("&nbsp;", "").strip()
  return "Edit Data" if is_edit else "Tambah Data"


def extract_form_inner(html: str) -> tuple[str, str, str, str]:
  action = re.search(r'<form[^>]*action="([^"]*)"', html)
  method = re.search(r"method_field\('([^']+)'\)", html)
  csrf = "{{ csrf_field() }} {{ method_field('" + (method.group(1) if method else "POST") + "') }}"
  form_open = action.group(0) if action else '<form method="POST"'

  body_m = re.search(r'<div class="modal-body">(.*?)</div>\s*<div class="modal-footer">', html, re.S)
  body = body_m.group(1).strip() if body_m else ""

  body = re.sub(r'<div class="row">\s*', "", body)
  body = re.sub(r'\s*</div>\s*$', "", body)
  body = re.sub(r'class="form-group col-md-12"\s*', 'class="fv-row mb-7" ', body)
  body = re.sub(r'class="col-form-label"', 'class="fw-semibold fs-6 mb-2"', body)
  body = add_solid_to_controls(body)

  submit_label = "Update Data" if "PATCH" in csrf or "PUT" in csrf else "Simpan Data"
  return action.group(1) if action else "#", csrf, body, submit_label


def build_modal(modal_id: str, title: str, action: str, csrf: str, body: str, submit_label: str, size: str = "mw-650px") -> str:
  return f'''<div class="modal fade" id="{modal_id}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered {size}">
        <div class="modal-content rounded">
            <div class="modal-header pb-0 border-0 justify-content-end">
                <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                    <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                </div>
            </div>
            <form action="{action}" method="POST" class="form-ajax">
                {csrf}
                <div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
                    <div class="text-center mb-10">
                        <h2 class="mb-3 fw-bold">{title}</h2>
                    </div>
                    {body}
                    <div class="text-center mt-8">
                        <button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btnSubmit">
                            <span class="indicator-label"><i class="ki-duotone ki-check fs-3"></i>{submit_label}</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
'''


def transform_file(path: Path) -> bool:
  html = path.read_text()
  if "form-ajax" in html and "modal-dialog-centered" in html and "ki-duotone ki-cross" in html:
    return False

  is_edit = "modal_edit" in path.name or "modalEdit" in html or "edit" in path.name.lower()
  is_password = "ubah_password" in path.name or "password" in path.name.lower()

  modal_id = "modal_edit" if is_edit else ("modal_password" if is_password else "modal_add")
  if "modalEditPengumuman" in html:
    modal_id = "modal_edit"

  title = extract_title(html, is_edit)
  if is_password:
    title = "Ubah Password"

  try:
    action, csrf, body, submit_label = extract_form_inner(html)
  except Exception:
    return False

  size = "mw-750px" if body.count("fv-row") > 4 or "ckeditor" in body.lower() or "textarea" in body.lower() else "mw-650px"
  new_html = build_modal(modal_id, title, action, csrf, body, submit_label, size)
  path.write_text(new_html)
  return True


def main():
  changed = 0
  for module in ADMIN_MODULES:
    partials = BASE / module / "partials"
    if not partials.exists():
      continue
    for f in sorted(partials.glob("*.blade.php")):
      if f.name in SKIP_FILES:
        continue
      if transform_file(f):
        print(f"updated: {f.relative_to(BASE)}")
        changed += 1
  print(f"Done. {changed} modal files updated.")


if __name__ == "__main__":
  main()
