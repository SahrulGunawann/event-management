<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainAnnotatorSelectorQaConfig extends \Google\Model
{
  protected $scorecardListType = GoogleCloudContactcenterinsightsV1mainAnnotatorSelectorQaConfigScorecardList::class;
  protected $scorecardListDataType = '';

  
  public function setScorecardList(GoogleCloudContactcenterinsightsV1mainAnnotatorSelectorQaConfigScorecardList $scorecardList)
  {
    $this->scorecardList = $scorecardList;
  }
  
  public function getScorecardList()
  {
    return $this->scorecardList;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainAnnotatorSelectorQaConfig::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainAnnotatorSelectorQaConfig');
