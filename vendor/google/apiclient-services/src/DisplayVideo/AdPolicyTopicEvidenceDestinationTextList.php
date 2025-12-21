<?php


namespace Google\Service\DisplayVideo;

class AdPolicyTopicEvidenceDestinationTextList extends \Google\Collection
{
  protected $collection_key = 'destinationTexts';
  
  public $destinationTexts;

  
  public function setDestinationTexts($destinationTexts)
  {
    $this->destinationTexts = $destinationTexts;
  }
  
  public function getDestinationTexts()
  {
    return $this->destinationTexts;
  }
}


class_alias(AdPolicyTopicEvidenceDestinationTextList::class, 'Google_Service_DisplayVideo_AdPolicyTopicEvidenceDestinationTextList');
