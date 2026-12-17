---
paths:
  - 'app/Filament/**/Pages/*.php'
---

# Pages

## One method per header action in Filament pages
`getHeaderActions()` only lists the actions: `return [$this->viewOnlineAction(), $this->deleteAction()];`. Each action is built in its own protected method named `{actionName}Action()` (Filament's convention: it resolves an action by name through that method), returning the action's class (`CreateAction`, `Action`…). Footer actions nested in an action's modal stay inline in their parent's method.
