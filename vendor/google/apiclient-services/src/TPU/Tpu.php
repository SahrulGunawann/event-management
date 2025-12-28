<?php


namespace Google\Service\TPU;

class Tpu extends \Google\Collection
{
  protected $collection_key = 'nodeSpec';
  protected $nodeSpecType = NodeSpec::class;
  protected $nodeSpecDataType = 'array';

  
  public function setNodeSpec($nodeSpec)
  {
    $this->nodeSpec = $nodeSpec;
  }
  
  public function getNodeSpec()
  {
    return $this->nodeSpec;
  }
}


class_alias(Tpu::class, 'Google_Service_TPU_Tpu');
