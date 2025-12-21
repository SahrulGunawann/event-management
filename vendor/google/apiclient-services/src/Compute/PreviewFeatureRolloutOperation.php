<?php


namespace Google\Service\Compute;

class PreviewFeatureRolloutOperation extends \Google\Model
{
  protected $rolloutInputType = PreviewFeatureRolloutOperationRolloutInput::class;
  protected $rolloutInputDataType = '';

  
  public function setRolloutInput(PreviewFeatureRolloutOperationRolloutInput $rolloutInput)
  {
    $this->rolloutInput = $rolloutInput;
  }
  
  public function getRolloutInput()
  {
    return $this->rolloutInput;
  }
}


class_alias(PreviewFeatureRolloutOperation::class, 'Google_Service_Compute_PreviewFeatureRolloutOperation');
