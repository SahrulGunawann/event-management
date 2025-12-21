<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1p2alpha1ImportDataOperationMetadata extends \Google\Collection
{
  protected $collection_key = 'partialFailures';
  
  public $createTime;
  
  public $dataset;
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
  
  public function setDataset($dataset)
  {
    $this->dataset = $dataset;
  }
  
  public function getDataset()
  {
    return $this->dataset;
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


class_alias(GoogleCloudDatalabelingV1p2alpha1ImportDataOperationMetadata::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1p2alpha1ImportDataOperationMetadata');
