<?php


namespace Google\Service\ServiceConsumerManagement;

class BatchingConfigProto extends \Google\Model
{
  protected $batchDescriptorType = BatchingDescriptorProto::class;
  protected $batchDescriptorDataType = '';
  protected $thresholdsType = BatchingSettingsProto::class;
  protected $thresholdsDataType = '';

  
  public function setBatchDescriptor(BatchingDescriptorProto $batchDescriptor)
  {
    $this->batchDescriptor = $batchDescriptor;
  }
  
  public function getBatchDescriptor()
  {
    return $this->batchDescriptor;
  }
  
  public function setThresholds(BatchingSettingsProto $thresholds)
  {
    $this->thresholds = $thresholds;
  }
  
  public function getThresholds()
  {
    return $this->thresholds;
  }
}


class_alias(BatchingConfigProto::class, 'Google_Service_ServiceConsumerManagement_BatchingConfigProto');
