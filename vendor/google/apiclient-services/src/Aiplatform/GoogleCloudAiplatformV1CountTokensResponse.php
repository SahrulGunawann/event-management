<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CountTokensResponse extends \Google\Collection
{
  protected $collection_key = 'promptTokensDetails';
  protected $promptTokensDetailsType = GoogleCloudAiplatformV1ModalityTokenCount::class;
  protected $promptTokensDetailsDataType = 'array';
  
  public $totalBillableCharacters;
  
  public $totalTokens;

  
  public function setPromptTokensDetails($promptTokensDetails)
  {
    $this->promptTokensDetails = $promptTokensDetails;
  }
  
  public function getPromptTokensDetails()
  {
    return $this->promptTokensDetails;
  }
  
  public function setTotalBillableCharacters($totalBillableCharacters)
  {
    $this->totalBillableCharacters = $totalBillableCharacters;
  }
  
  public function getTotalBillableCharacters()
  {
    return $this->totalBillableCharacters;
  }
  
  public function setTotalTokens($totalTokens)
  {
    $this->totalTokens = $totalTokens;
  }
  
  public function getTotalTokens()
  {
    return $this->totalTokens;
  }
}


class_alias(GoogleCloudAiplatformV1CountTokensResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CountTokensResponse');
