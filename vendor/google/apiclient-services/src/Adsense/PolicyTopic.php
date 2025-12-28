<?php


namespace Google\Service\Adsense;

class PolicyTopic extends \Google\Model
{
  
  public const TYPE_POLICY_TOPIC_TYPE_UNSPECIFIED = 'POLICY_TOPIC_TYPE_UNSPECIFIED';
  
  public const TYPE_POLICY = 'POLICY';
  
  public const TYPE_ADVERTISER_PREFERENCE = 'ADVERTISER_PREFERENCE';
  
  public const TYPE_REGULATORY = 'REGULATORY';
  
  public $mustFix;
  
  public $topic;
  
  public $type;

  
  public function setMustFix($mustFix)
  {
    $this->mustFix = $mustFix;
  }
  
  public function getMustFix()
  {
    return $this->mustFix;
  }
  
  public function setTopic($topic)
  {
    $this->topic = $topic;
  }
  
  public function getTopic()
  {
    return $this->topic;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(PolicyTopic::class, 'Google_Service_Adsense_PolicyTopic');
