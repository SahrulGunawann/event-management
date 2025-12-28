<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EventMetadata extends \Google\Collection
{
  protected $collection_key = 'longRunningToolIds';
  
  public $branch;
  
  public $customMetadata;
  protected $groundingMetadataType = GoogleCloudAiplatformV1GroundingMetadata::class;
  protected $groundingMetadataDataType = '';
  
  public $interrupted;
  
  public $longRunningToolIds;
  
  public $partial;
  
  public $turnComplete;

  
  public function setBranch($branch)
  {
    $this->branch = $branch;
  }
  
  public function getBranch()
  {
    return $this->branch;
  }
  
  public function setCustomMetadata($customMetadata)
  {
    $this->customMetadata = $customMetadata;
  }
  
  public function getCustomMetadata()
  {
    return $this->customMetadata;
  }
  
  public function setGroundingMetadata(GoogleCloudAiplatformV1GroundingMetadata $groundingMetadata)
  {
    $this->groundingMetadata = $groundingMetadata;
  }
  
  public function getGroundingMetadata()
  {
    return $this->groundingMetadata;
  }
  
  public function setInterrupted($interrupted)
  {
    $this->interrupted = $interrupted;
  }
  
  public function getInterrupted()
  {
    return $this->interrupted;
  }
  
  public function setLongRunningToolIds($longRunningToolIds)
  {
    $this->longRunningToolIds = $longRunningToolIds;
  }
  
  public function getLongRunningToolIds()
  {
    return $this->longRunningToolIds;
  }
  
  public function setPartial($partial)
  {
    $this->partial = $partial;
  }
  
  public function getPartial()
  {
    return $this->partial;
  }
  
  public function setTurnComplete($turnComplete)
  {
    $this->turnComplete = $turnComplete;
  }
  
  public function getTurnComplete()
  {
    return $this->turnComplete;
  }
}


class_alias(GoogleCloudAiplatformV1EventMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EventMetadata');
