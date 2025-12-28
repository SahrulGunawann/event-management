<?php


namespace Google\Service\Dataproc;

class PropertiesInfo extends \Google\Model
{
  protected $autotuningPropertiesType = ValueInfo::class;
  protected $autotuningPropertiesDataType = 'map';

  
  public function setAutotuningProperties($autotuningProperties)
  {
    $this->autotuningProperties = $autotuningProperties;
  }
  
  public function getAutotuningProperties()
  {
    return $this->autotuningProperties;
  }
}


class_alias(PropertiesInfo::class, 'Google_Service_Dataproc_PropertiesInfo');
