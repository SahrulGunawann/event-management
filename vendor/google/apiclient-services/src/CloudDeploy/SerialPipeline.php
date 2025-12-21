<?php


namespace Google\Service\CloudDeploy;

class SerialPipeline extends \Google\Collection
{
  protected $collection_key = 'stages';
  protected $stagesType = Stage::class;
  protected $stagesDataType = 'array';

  
  public function setStages($stages)
  {
    $this->stages = $stages;
  }
  
  public function getStages()
  {
    return $this->stages;
  }
}


class_alias(SerialPipeline::class, 'Google_Service_CloudDeploy_SerialPipeline');
