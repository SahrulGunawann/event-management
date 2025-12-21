<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3SafetySettingsRaiSettingsCategoryFilter extends \Google\Model
{
  
  public const CATEGORY_SAFETY_CATEGORY_UNSPECIFIED = 'SAFETY_CATEGORY_UNSPECIFIED';
  
  public const CATEGORY_DANGEROUS_CONTENT = 'DANGEROUS_CONTENT';
  
  public const CATEGORY_HATE_SPEECH = 'HATE_SPEECH';
  
  public const CATEGORY_HARASSMENT = 'HARASSMENT';
  
  public const CATEGORY_SEXUALLY_EXPLICIT_CONTENT = 'SEXUALLY_EXPLICIT_CONTENT';
  
  public const FILTER_LEVEL_SAFETY_FILTER_LEVEL_UNSPECIFIED = 'SAFETY_FILTER_LEVEL_UNSPECIFIED';
  
  public const FILTER_LEVEL_BLOCK_NONE = 'BLOCK_NONE';
  
  public const FILTER_LEVEL_BLOCK_FEW = 'BLOCK_FEW';
  
  public const FILTER_LEVEL_BLOCK_SOME = 'BLOCK_SOME';
  
  public const FILTER_LEVEL_BLOCK_MOST = 'BLOCK_MOST';
  
  public $category;
  
  public $filterLevel;

  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setFilterLevel($filterLevel)
  {
    $this->filterLevel = $filterLevel;
  }
  
  public function getFilterLevel()
  {
    return $this->filterLevel;
  }
}


class_alias(GoogleCloudDialogflowCxV3SafetySettingsRaiSettingsCategoryFilter::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3SafetySettingsRaiSettingsCategoryFilter');
