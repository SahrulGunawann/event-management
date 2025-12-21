<?php


namespace Google\Service\SecurityCommandCenter;

class VertexAi extends \Google\Collection
{
  protected $collection_key = 'pipelines';
  protected $datasetsType = Dataset::class;
  protected $datasetsDataType = 'array';
  protected $pipelinesType = Pipeline::class;
  protected $pipelinesDataType = 'array';

  
  public function setDatasets($datasets)
  {
    $this->datasets = $datasets;
  }
  
  public function getDatasets()
  {
    return $this->datasets;
  }
  
  public function setPipelines($pipelines)
  {
    $this->pipelines = $pipelines;
  }
  
  public function getPipelines()
  {
    return $this->pipelines;
  }
}


class_alias(VertexAi::class, 'Google_Service_SecurityCommandCenter_VertexAi');
