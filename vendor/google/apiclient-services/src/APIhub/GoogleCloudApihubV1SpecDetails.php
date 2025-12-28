<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1SpecDetails extends \Google\Model
{
  
  public $description;
  protected $openApiSpecDetailsType = GoogleCloudApihubV1OpenApiSpecDetails::class;
  protected $openApiSpecDetailsDataType = '';

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setOpenApiSpecDetails(GoogleCloudApihubV1OpenApiSpecDetails $openApiSpecDetails)
  {
    $this->openApiSpecDetails = $openApiSpecDetails;
  }
  
  public function getOpenApiSpecDetails()
  {
    return $this->openApiSpecDetails;
  }
}


class_alias(GoogleCloudApihubV1SpecDetails::class, 'Google_Service_APIhub_GoogleCloudApihubV1SpecDetails');
