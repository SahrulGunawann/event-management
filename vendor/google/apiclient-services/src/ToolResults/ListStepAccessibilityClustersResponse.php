<?php


namespace Google\Service\ToolResults;

class ListStepAccessibilityClustersResponse extends \Google\Collection
{
  protected $collection_key = 'clusters';
  protected $clustersType = SuggestionClusterProto::class;
  protected $clustersDataType = 'array';
  
  public $name;

  
  public function setClusters($clusters)
  {
    $this->clusters = $clusters;
  }
  
  public function getClusters()
  {
    return $this->clusters;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(ListStepAccessibilityClustersResponse::class, 'Google_Service_ToolResults_ListStepAccessibilityClustersResponse');
