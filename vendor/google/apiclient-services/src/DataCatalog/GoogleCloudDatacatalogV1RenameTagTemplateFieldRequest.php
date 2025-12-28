<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1RenameTagTemplateFieldRequest extends \Google\Model
{
  
  public $newTagTemplateFieldId;

  
  public function setNewTagTemplateFieldId($newTagTemplateFieldId)
  {
    $this->newTagTemplateFieldId = $newTagTemplateFieldId;
  }
  
  public function getNewTagTemplateFieldId()
  {
    return $this->newTagTemplateFieldId;
  }
}


class_alias(GoogleCloudDatacatalogV1RenameTagTemplateFieldRequest::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1RenameTagTemplateFieldRequest');
