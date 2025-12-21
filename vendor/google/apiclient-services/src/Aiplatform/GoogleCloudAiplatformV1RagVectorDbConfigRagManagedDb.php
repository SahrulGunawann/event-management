<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RagVectorDbConfigRagManagedDb extends \Google\Model
{
  protected $annType = GoogleCloudAiplatformV1RagVectorDbConfigRagManagedDbANN::class;
  protected $annDataType = '';
  protected $knnType = GoogleCloudAiplatformV1RagVectorDbConfigRagManagedDbKNN::class;
  protected $knnDataType = '';

  
  public function setAnn(GoogleCloudAiplatformV1RagVectorDbConfigRagManagedDbANN $ann)
  {
    $this->ann = $ann;
  }
  
  public function getAnn()
  {
    return $this->ann;
  }
  
  public function setKnn(GoogleCloudAiplatformV1RagVectorDbConfigRagManagedDbKNN $knn)
  {
    $this->knn = $knn;
  }
  
  public function getKnn()
  {
    return $this->knn;
  }
}


class_alias(GoogleCloudAiplatformV1RagVectorDbConfigRagManagedDb::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RagVectorDbConfigRagManagedDb');
