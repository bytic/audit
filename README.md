# audit
Audit bundle for bytic framework

Requires PHP 8.0 or later. PSR HTTP Message 1.x and 2.x and Symfony VarDumper
6.x, 7.x, and 8.x are supported, subject to each dependency's PHP requirements.

The audit list shows metadata under an expandable details control. For standard
PSR-7 requests, the recorded IP is `REMOTE_ADDR`; configure trusted proxies in
the application if the original client address is needed. Bytic HTTP requests
continue to use their configured client IP handling.

#### INSPIRATION
* https://github.com/sonata-project/EntityAuditBundle
* https://github.com/bedezign/yii2-audit
* https://github.com/Sammaye/yii2-audittrail
* https://github.com/asinfotrack/yii2-audittrail
* https://github.com/Cranky4/change-log-behavior
* https://github.com/seancheung/history
  
* https://github.com/laravel-enso/history-tracker
* https://packagist.org/packages/venturecraft/revisionable
* https://github.com/orisintel/laravel-model-auditlog
* https://github.com/owen-it/laravel-auditing-doc
* https://github.com/stillosprd/audit