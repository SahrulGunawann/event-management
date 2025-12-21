<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FindNeighborsRequestQuery extends \Google\Model
{
  
  public $approximateNeighborCount;
  protected $datapointType = GoogleCloudAiplatformV1IndexDatapoint::class;
  protected $datapointDataType = '';
  
  public $fractionLeafNodesToSearchOverride;
  
  public $neighborCount;
  
  public $perCrowdingAttributeNeighborCount;
  protected $rrfType = GoogleCloudAiplatformV1FindNeighborsRequestQueryRRF::class;
  protected $rrfDataType = '';

  
  public function setApproximateNeighborCount($approximateNeighborCount)
  {
    $this->approximateNeighborCount = $approximateNeighborCount;
  }
  
  public function getApproximateNeighborCount()
  {
    return $this->approximateNeighborCount;
  }
  
  public function setDatapoint(GoogleCloudAiplatformV1IndexDatapoint $datapoint)
  {
    $this->datapoint = $datapoint;
  }
  
  public function getDatapoint()
  {
    return $this->datapoint;
  }
  public function setFractionLeafNodesToSearchOverride($fractionLeafNodesToSearchOverride)
  {
    $this->fractionLeafNodesToSearchOverride = $fractionLeafNodesToSearchOverride;
  }
  public function getFractionLeafNodesToSearchOverride()
  {
    return $this->fractionLeafNodesToSearchOverride;
  }
  
  public function setNeighborCount($neighborCount)
  {
    $this->neighborCount = $neighborCount;
  }
  
  public function getNeighborCount()
  {
    return $this->neighborCount;
  }
  
  public function setPerCrowdingAttributeNeighborCount($perCrowdingAttributeNeighborCount)
  {
    $this->perCrowdingAttributeNeighborCount = $perCrowdingAttributeNeighborCount;
  }
  
  public function getPerCrowdingAttributeNeighborCount()
  {
    return $this->perCrowdingAttributeNeighborCount;
  }
  
  public function setRrf(GoogleCloudAiplatformV1FindNeighborsRequestQueryRRF $rrf)
  {
    $this->rrf = $rrf;
  }
  
  public function getRrf()
  {
    return $this->rrf;
  }
}


class_alias(GoogleCloudAiplatformV1FindNeighborsRequestQuery::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FindNeighborsRequestQuery');
