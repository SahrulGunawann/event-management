<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1AnnotatorSelectorQaConfig extends \Google\Model
{
  protected $scorecardListType = GoogleCloudContactcenterinsightsV1AnnotatorSelectorQaConfigScorecardList::class;
  protected $scorecardListDataType = '';

  
  public function setScorecardList(GoogleCloudContactcenterinsightsV1AnnotatorSelectorQaConfigScorecardList $scorecardList)
  {
    $this->scorecardList = $scorecardList;
  }
  
  public function getScorecardList()
  {
    return $this->scorecardList;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1AnnotatorSelectorQaConfig::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1AnnotatorSelectorQaConfig');
