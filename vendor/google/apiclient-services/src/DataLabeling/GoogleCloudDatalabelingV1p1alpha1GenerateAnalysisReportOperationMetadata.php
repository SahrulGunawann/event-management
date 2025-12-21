<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1p1alpha1GenerateAnalysisReportOperationMetadata extends \Google\Model
{
  
  public $createTime;
  
  public $dataset;

  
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
}


class_alias(GoogleCloudDatalabelingV1p1alpha1GenerateAnalysisReportOperationMetadata::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1p1alpha1GenerateAnalysisReportOperationMetadata');
