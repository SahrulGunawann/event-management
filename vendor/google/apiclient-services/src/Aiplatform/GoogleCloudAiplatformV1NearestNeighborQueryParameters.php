<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1NearestNeighborQueryParameters extends \Google\Model
{
  
  public $approximateNeighborCandidates;
  
  public $leafNodesSearchFraction;

  
  public function setApproximateNeighborCandidates($approximateNeighborCandidates)
  {
    $this->approximateNeighborCandidates = $approximateNeighborCandidates;
  }
  
  public function getApproximateNeighborCandidates()
  {
    return $this->approximateNeighborCandidates;
  }
  public function setLeafNodesSearchFraction($leafNodesSearchFraction)
  {
    $this->leafNodesSearchFraction = $leafNodesSearchFraction;
  }
  public function getLeafNodesSearchFraction()
  {
    return $this->leafNodesSearchFraction;
  }
}


class_alias(GoogleCloudAiplatformV1NearestNeighborQueryParameters::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1NearestNeighborQueryParameters');
