<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainPhraseMatchData extends \Google\Model
{
  
  public $displayName;
  
  public $phraseMatcher;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setPhraseMatcher($phraseMatcher)
  {
    $this->phraseMatcher = $phraseMatcher;
  }
  
  public function getPhraseMatcher()
  {
    return $this->phraseMatcher;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainPhraseMatchData::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainPhraseMatchData');
