<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1SmartReplyData extends \Google\Model
{
  
  public $confidenceScore;
  
  public $metadata;
  
  public $queryRecord;
  
  public $reply;

  public function setConfidenceScore($confidenceScore)
  {
    $this->confidenceScore = $confidenceScore;
  }
  public function getConfidenceScore()
  {
    return $this->confidenceScore;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setQueryRecord($queryRecord)
  {
    $this->queryRecord = $queryRecord;
  }
  
  public function getQueryRecord()
  {
    return $this->queryRecord;
  }
  
  public function setReply($reply)
  {
    $this->reply = $reply;
  }
  
  public function getReply()
  {
    return $this->reply;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1SmartReplyData::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1SmartReplyData');
