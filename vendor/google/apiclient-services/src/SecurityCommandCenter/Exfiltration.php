<?php


namespace Google\Service\SecurityCommandCenter;

class Exfiltration extends \Google\Collection
{
  protected $collection_key = 'targets';
  protected $sourcesType = ExfilResource::class;
  protected $sourcesDataType = 'array';
  protected $targetsType = ExfilResource::class;
  protected $targetsDataType = 'array';
  
  public $totalExfiltratedBytes;

  
  public function setSources($sources)
  {
    $this->sources = $sources;
  }
  
  public function getSources()
  {
    return $this->sources;
  }
  
  public function setTargets($targets)
  {
    $this->targets = $targets;
  }
  
  public function getTargets()
  {
    return $this->targets;
  }
  
  public function setTotalExfiltratedBytes($totalExfiltratedBytes)
  {
    $this->totalExfiltratedBytes = $totalExfiltratedBytes;
  }
  
  public function getTotalExfiltratedBytes()
  {
    return $this->totalExfiltratedBytes;
  }
}


class_alias(Exfiltration::class, 'Google_Service_SecurityCommandCenter_Exfiltration');
