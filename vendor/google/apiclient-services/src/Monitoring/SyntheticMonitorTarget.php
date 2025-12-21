<?php


namespace Google\Service\Monitoring;

class SyntheticMonitorTarget extends \Google\Model
{
  protected $cloudFunctionV2Type = CloudFunctionV2Target::class;
  protected $cloudFunctionV2DataType = '';

  
  public function setCloudFunctionV2(CloudFunctionV2Target $cloudFunctionV2)
  {
    $this->cloudFunctionV2 = $cloudFunctionV2;
  }
  
  public function getCloudFunctionV2()
  {
    return $this->cloudFunctionV2;
  }
}


class_alias(SyntheticMonitorTarget::class, 'Google_Service_Monitoring_SyntheticMonitorTarget');
