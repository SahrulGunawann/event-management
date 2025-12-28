<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1p1alpha1CreateInstructionMetadata extends \Google\Collection
{
  protected $collection_key = 'partialFailures';
  
  public $createTime;
  
  public $instruction;
  protected $partialFailuresType = GoogleRpcStatus::class;
  protected $partialFailuresDataType = 'array';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setInstruction($instruction)
  {
    $this->instruction = $instruction;
  }
  
  public function getInstruction()
  {
    return $this->instruction;
  }
  
  public function setPartialFailures($partialFailures)
  {
    $this->partialFailures = $partialFailures;
  }
  
  public function getPartialFailures()
  {
    return $this->partialFailures;
  }
}


class_alias(GoogleCloudDatalabelingV1p1alpha1CreateInstructionMetadata::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1p1alpha1CreateInstructionMetadata');
