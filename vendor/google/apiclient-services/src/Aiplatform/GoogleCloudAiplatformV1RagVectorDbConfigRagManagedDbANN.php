<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RagVectorDbConfigRagManagedDbANN extends \Google\Model
{
  
  public $leafCount;
  
  public $treeDepth;

  
  public function setLeafCount($leafCount)
  {
    $this->leafCount = $leafCount;
  }
  
  public function getLeafCount()
  {
    return $this->leafCount;
  }
  
  public function setTreeDepth($treeDepth)
  {
    $this->treeDepth = $treeDepth;
  }
  
  public function getTreeDepth()
  {
    return $this->treeDepth;
  }
}


class_alias(GoogleCloudAiplatformV1RagVectorDbConfigRagManagedDbANN::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RagVectorDbConfigRagManagedDbANN');
