<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ReadFeatureValuesResponse extends \Google\Model
{
  protected $entityViewType = GoogleCloudAiplatformV1ReadFeatureValuesResponseEntityView::class;
  protected $entityViewDataType = '';
  protected $headerType = GoogleCloudAiplatformV1ReadFeatureValuesResponseHeader::class;
  protected $headerDataType = '';

  
  public function setEntityView(GoogleCloudAiplatformV1ReadFeatureValuesResponseEntityView $entityView)
  {
    $this->entityView = $entityView;
  }
  
  public function getEntityView()
  {
    return $this->entityView;
  }
  
  public function setHeader(GoogleCloudAiplatformV1ReadFeatureValuesResponseHeader $header)
  {
    $this->header = $header;
  }
  
  public function getHeader()
  {
    return $this->header;
  }
}


class_alias(GoogleCloudAiplatformV1ReadFeatureValuesResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ReadFeatureValuesResponse');
