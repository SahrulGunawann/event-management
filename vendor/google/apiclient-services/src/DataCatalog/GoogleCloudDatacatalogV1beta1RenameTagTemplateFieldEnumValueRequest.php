<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1beta1RenameTagTemplateFieldEnumValueRequest extends \Google\Model
{
  public $newEnumValueDisplayName;

  public function setNewEnumValueDisplayName($newEnumValueDisplayName)
  {
    $this->newEnumValueDisplayName = $newEnumValueDisplayName;
  }
  public function getNewEnumValueDisplayName()
  {
    return $this->newEnumValueDisplayName;
  }
}


class_alias(GoogleCloudDatacatalogV1beta1RenameTagTemplateFieldEnumValueRequest::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1beta1RenameTagTemplateFieldEnumValueRequest');
