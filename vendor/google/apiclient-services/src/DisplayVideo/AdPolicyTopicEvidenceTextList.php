<?php


namespace Google\Service\DisplayVideo;

class AdPolicyTopicEvidenceTextList extends \Google\Collection
{
  protected $collection_key = 'texts';
  
  public $texts;

  
  public function setTexts($texts)
  {
    $this->texts = $texts;
  }
  
  public function getTexts()
  {
    return $this->texts;
  }
}


class_alias(AdPolicyTopicEvidenceTextList::class, 'Google_Service_DisplayVideo_AdPolicyTopicEvidenceTextList');
