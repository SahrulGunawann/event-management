<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1SetConfigRequest extends \Google\Model
{
  
  public const CATALOG_UI_EXPERIENCE_CATALOG_UI_EXPERIENCE_UNSPECIFIED = 'CATALOG_UI_EXPERIENCE_UNSPECIFIED';
  
  public const CATALOG_UI_EXPERIENCE_CATALOG_UI_EXPERIENCE_ENABLED = 'CATALOG_UI_EXPERIENCE_ENABLED';
  
  public const CATALOG_UI_EXPERIENCE_CATALOG_UI_EXPERIENCE_DISABLED = 'CATALOG_UI_EXPERIENCE_DISABLED';
  
  public const TAG_TEMPLATE_MIGRATION_TAG_TEMPLATE_MIGRATION_UNSPECIFIED = 'TAG_TEMPLATE_MIGRATION_UNSPECIFIED';
  
  public const TAG_TEMPLATE_MIGRATION_TAG_TEMPLATE_MIGRATION_ENABLED = 'TAG_TEMPLATE_MIGRATION_ENABLED';
  
  public const TAG_TEMPLATE_MIGRATION_TAG_TEMPLATE_MIGRATION_DISABLED = 'TAG_TEMPLATE_MIGRATION_DISABLED';
  
  public $catalogUiExperience;
  
  public $tagTemplateMigration;

  
  public function setCatalogUiExperience($catalogUiExperience)
  {
    $this->catalogUiExperience = $catalogUiExperience;
  }
  
  public function getCatalogUiExperience()
  {
    return $this->catalogUiExperience;
  }
  
  public function setTagTemplateMigration($tagTemplateMigration)
  {
    $this->tagTemplateMigration = $tagTemplateMigration;
  }
  
  public function getTagTemplateMigration()
  {
    return $this->tagTemplateMigration;
  }
}


class_alias(GoogleCloudDatacatalogV1SetConfigRequest::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1SetConfigRequest');
