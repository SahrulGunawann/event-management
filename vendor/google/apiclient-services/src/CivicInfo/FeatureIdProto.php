<?php


namespace Google\Service\CivicInfo;

class FeatureIdProto extends \Google\Model
{
  
  public $cellId;
  
  public $fprint;
  protected $temporaryDataType = MessageSet::class;
  protected $temporaryDataDataType = '';

  
  public function setCellId($cellId)
  {
    $this->cellId = $cellId;
  }
  
  public function getCellId()
  {
    return $this->cellId;
  }
  
  public function setFprint($fprint)
  {
    $this->fprint = $fprint;
  }
  
  public function getFprint()
  {
    return $this->fprint;
  }
  
  public function setTemporaryData(MessageSet $temporaryData)
  {
    $this->temporaryData = $temporaryData;
  }
  
  public function getTemporaryData()
  {
    return $this->temporaryData;
  }
}


class_alias(FeatureIdProto::class, 'Google_Service_CivicInfo_FeatureIdProto');
