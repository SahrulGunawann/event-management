<?php


namespace Google\Service\CloudDeploy;

class DeployPolicyResourceSelector extends \Google\Model
{
  protected $deliveryPipelineType = DeliveryPipelineAttribute::class;
  protected $deliveryPipelineDataType = '';
  protected $targetType = TargetAttribute::class;
  protected $targetDataType = '';

  
  public function setDeliveryPipeline(DeliveryPipelineAttribute $deliveryPipeline)
  {
    $this->deliveryPipeline = $deliveryPipeline;
  }
  
  public function getDeliveryPipeline()
  {
    return $this->deliveryPipeline;
  }
  
  public function setTarget(TargetAttribute $target)
  {
    $this->target = $target;
  }
  
  public function getTarget()
  {
    return $this->target;
  }
}


class_alias(DeployPolicyResourceSelector::class, 'Google_Service_CloudDeploy_DeployPolicyResourceSelector');
