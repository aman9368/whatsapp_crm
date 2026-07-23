Act as a Senior Laravel Architect with 15+ years of experience.

remove message_template migration file and remove table from database and create below three migration and migrate to create three tables in database

Create three migration files.

=========================================
Table 1 : whatsapp_templates
=========================================

Fields:

- id (Primary Key)
- meta_template_id (Unique)
- meta_business_id (Indexed)
- name
- language
- category
- sub_category (nullable)
- parameter_format
- status
- disable_ios_autofill
- is_primary_device_delivery_only
- synced_at (nullable timestamp)
- created_at
- updated_at

Notes:
- meta_template_id is the Template ID returned by Meta.
- meta_business_id is the WhatsApp Business Account (WABA) ID.
- name should also be indexed because templates are searched by name.

=========================================
Table 2 : whatsapp_template_components
=========================================

Fields:

- id
- template_id (Foreign Key → whatsapp_templates.id)
- type
- format (nullable)
- text (nullable, long text)
- example_json (nullable JSON)
- sort_order (default 0)
- created_at

Requirements:
- Add foreign key with cascadeOnDelete().
- Add index on template_id.
- Add index on type.
- Do NOT add updated_at because Meta components never change individually.

=========================================
Table 3 : whatsapp_template_buttons
=========================================

Fields:

- id
- template_id (Foreign Key → whatsapp_templates.id)
- button_type
- text
- url (nullable)
- phone (nullable)
- payload (nullable)
- sort_order (default 0)

Requirements:
- Add foreign key with cascadeOnDelete().
- Add index on template_id.
- Add index on button_type.
- Do NOT add timestamps because buttons are synchronized from Meta and do not require created_at or updated_at.

=========================================
Additional Requirements
=========================================

- Follow Laravel migration naming conventions.
- Return complete migration files.
- Explain why each database type was chosen.
- Mention any indexes or constraints added and why.
- Keep the schema optimized for fast searching, syncing from Meta, and displaying template lists in a WhatsApp CRM.