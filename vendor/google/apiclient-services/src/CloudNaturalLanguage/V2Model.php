<?php


namespace Google\Service\CloudNaturalLanguage;

class V2Model extends \Google\Model
{
  
  public $contentCategoriesVersion;

  
  public function setContentCategoriesVersion($contentCategoriesVersion)
  {
    $this->contentCategoriesVersion = $contentCategoriesVersion;
  }
  
  public function getContentCategoriesVersion()
  {
    return $this->contentCategoriesVersion;
  }
}


class_alias(V2Model::class, 'Google_Service_CloudNaturalLanguage_V2Model');
