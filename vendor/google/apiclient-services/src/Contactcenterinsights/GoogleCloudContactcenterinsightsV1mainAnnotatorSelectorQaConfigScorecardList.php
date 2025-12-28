<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainAnnotatorSelectorQaConfigScorecardList extends \Google\Collection
{
  protected $collection_key = 'qaScorecardRevisions';
  
  public $qaScorecardRevisions;

  
  public function setQaScorecardRevisions($qaScorecardRevisions)
  {
    $this->qaScorecardRevisions = $qaScorecardRevisions;
  }
  
  public function getQaScorecardRevisions()
  {
    return $this->qaScorecardRevisions;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainAnnotatorSelectorQaConfigScorecardList::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainAnnotatorSelectorQaConfigScorecardList');
