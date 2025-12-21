<?php


namespace Google\Service\Sheets;

class LookerDataSourceSpec extends \Google\Model
{
  
  public $explore;
  
  public $instanceUri;
  
  public $model;

  
  public function setExplore($explore)
  {
    $this->explore = $explore;
  }
  
  public function getExplore()
  {
    return $this->explore;
  }
  
  public function setInstanceUri($instanceUri)
  {
    $this->instanceUri = $instanceUri;
  }
  
  public function getInstanceUri()
  {
    return $this->instanceUri;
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


class_alias(LookerDataSourceSpec::class, 'Google_Service_Sheets_LookerDataSourceSpec');
