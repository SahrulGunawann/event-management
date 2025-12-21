<?php


namespace Google\Service\CloudSearch;

class PossiblyTrimmedModel extends \Google\Model
{
  
  public $isTrimmed;
  
  public $model;

  
  public function setIsTrimmed($isTrimmed)
  {
    $this->isTrimmed = $isTrimmed;
  }
  
  public function getIsTrimmed()
  {
    return $this->isTrimmed;
  }
  
  public function setModel($model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
  }
}


class_alias(PossiblyTrimmedModel::class, 'Google_Service_CloudSearch_PossiblyTrimmedModel');
