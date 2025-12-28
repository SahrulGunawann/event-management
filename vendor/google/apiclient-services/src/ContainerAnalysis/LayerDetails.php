<?php


namespace Google\Service\ContainerAnalysis;

class LayerDetails extends \Google\Collection
{
  protected $collection_key = 'baseImages';
  protected $baseImagesType = BaseImage::class;
  protected $baseImagesDataType = 'array';
  
  public $chainId;
  
  public $command;
  
  public $diffId;
  
  public $index;

  
  public function setBaseImages($baseImages)
  {
    $this->baseImages = $baseImages;
  }
  
  public function getBaseImages()
  {
    return $this->baseImages;
  }
  
  public function setChainId($chainId)
  {
    $this->chainId = $chainId;
  }
  
  public function getChainId()
  {
    return $this->chainId;
  }
  
  public function setCommand($command)
  {
    $this->command = $command;
  }
  
  public function getCommand()
  {
    return $this->command;
  }
  
  public function setDiffId($diffId)
  {
    $this->diffId = $diffId;
  }
  
  public function getDiffId()
  {
    return $this->diffId;
  }
  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
}


class_alias(LayerDetails::class, 'Google_Service_ContainerAnalysis_LayerDetails');
