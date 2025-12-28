<?php


namespace Google\Service\MigrationCenterAPI;

class ErrorFrame extends \Google\Collection
{
  protected $collection_key = 'violations';
  
  public $ingestionTime;
  
  public $name;
  protected $originalFrameType = AssetFrame::class;
  protected $originalFrameDataType = '';
  protected $violationsType = FrameViolationEntry::class;
  protected $violationsDataType = 'array';

  
  public function setIngestionTime($ingestionTime)
  {
    $this->ingestionTime = $ingestionTime;
  }
  
  public function getIngestionTime()
  {
    return $this->ingestionTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOriginalFrame(AssetFrame $originalFrame)
  {
    $this->originalFrame = $originalFrame;
  }
  
  public function getOriginalFrame()
  {
    return $this->originalFrame;
  }
  
  public function setViolations($violations)
  {
    $this->violations = $violations;
  }
  
  public function getViolations()
  {
    return $this->violations;
  }
}


class_alias(ErrorFrame::class, 'Google_Service_MigrationCenterAPI_ErrorFrame');
