<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3SafetySettingsRaiSettings extends \Google\Collection
{
  protected $collection_key = 'categoryFilters';
  protected $categoryFiltersType = GoogleCloudDialogflowCxV3SafetySettingsRaiSettingsCategoryFilter::class;
  protected $categoryFiltersDataType = 'array';

  
  public function setCategoryFilters($categoryFilters)
  {
    $this->categoryFilters = $categoryFilters;
  }
  
  public function getCategoryFilters()
  {
    return $this->categoryFilters;
  }
}


class_alias(GoogleCloudDialogflowCxV3SafetySettingsRaiSettings::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3SafetySettingsRaiSettings');
