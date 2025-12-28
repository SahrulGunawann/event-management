<?php


namespace Google\Service\Dataproc;

class NativeSqlExecutionUiData extends \Google\Collection
{
  protected $collection_key = 'fallbackNodeToReason';
  
  public $description;
  
  public $executionId;
  
  public $fallbackDescription;
  protected $fallbackNodeToReasonType = FallbackReason::class;
  protected $fallbackNodeToReasonDataType = 'array';
  
  public $numFallbackNodes;
  
  public $numNativeNodes;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setExecutionId($executionId)
  {
    $this->executionId = $executionId;
  }
  
  public function getExecutionId()
  {
    return $this->executionId;
  }
  
  public function setFallbackDescription($fallbackDescription)
  {
    $this->fallbackDescription = $fallbackDescription;
  }
  
  public function getFallbackDescription()
  {
    return $this->fallbackDescription;
  }
  
  public function setFallbackNodeToReason($fallbackNodeToReason)
  {
    $this->fallbackNodeToReason = $fallbackNodeToReason;
  }
  
  public function getFallbackNodeToReason()
  {
    return $this->fallbackNodeToReason;
  }
  
  public function setNumFallbackNodes($numFallbackNodes)
  {
    $this->numFallbackNodes = $numFallbackNodes;
  }
  
  public function getNumFallbackNodes()
  {
    return $this->numFallbackNodes;
  }
  
  public function setNumNativeNodes($numNativeNodes)
  {
    $this->numNativeNodes = $numNativeNodes;
  }
  
  public function getNumNativeNodes()
  {
    return $this->numNativeNodes;
  }
}


class_alias(NativeSqlExecutionUiData::class, 'Google_Service_Dataproc_NativeSqlExecutionUiData');
