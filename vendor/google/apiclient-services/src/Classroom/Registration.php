<?php


namespace Google\Service\Classroom;

class Registration extends \Google\Model
{
  protected $cloudPubsubTopicType = CloudPubsubTopic::class;
  protected $cloudPubsubTopicDataType = '';
  
  public $expiryTime;
  protected $feedType = Feed::class;
  protected $feedDataType = '';
  
  public $registrationId;

  
  public function setCloudPubsubTopic(CloudPubsubTopic $cloudPubsubTopic)
  {
    $this->cloudPubsubTopic = $cloudPubsubTopic;
  }
  
  public function getCloudPubsubTopic()
  {
    return $this->cloudPubsubTopic;
  }
  
  public function setExpiryTime($expiryTime)
  {
    $this->expiryTime = $expiryTime;
  }
  
  public function getExpiryTime()
  {
    return $this->expiryTime;
  }
  
  public function setFeed(Feed $feed)
  {
    $this->feed = $feed;
  }
  
  public function getFeed()
  {
    return $this->feed;
  }
  
  public function setRegistrationId($registrationId)
  {
    $this->registrationId = $registrationId;
  }
  
  public function getRegistrationId()
  {
    return $this->registrationId;
  }
}


class_alias(Registration::class, 'Google_Service_Classroom_Registration');
