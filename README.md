# Glossary Tooltip

## Installation

1. Copy the module into `web/modules/custom/glossary_tooltip`.
2. Enable the module:
   ```bash
   drush en glossary_tooltip -y
   drush cr
   ```

---

## Managing Terms

### 🔹 Option 1: Custom glossary entities

- Admin page: [`/admin/content/glossary-tooltip`](../admin/content/glossary-tooltip)  
- Provides a custom content entity type `glossary_tooltip_term`.  
- Each entity has the following fields:
  - **Word** — the word or phrase to highlight  
  - **Definition** — the full definition/description  
  - **Published** — controls whether the term is publicly visible  

![Glossary admin page](screenshots/admin.png)

---

### 🔹 Option 2: Taxonomy terms

- Works with **all vocabularies** (`taxonomy_vocabulary`).  
- For each taxonomy term:
  - The **Name** is used as the glossary word  
  - The **Description** is used as the definition (HTML stripped to plain text)  
- Canonical page for each taxonomy term: `/taxonomy/term/{id}`  


---