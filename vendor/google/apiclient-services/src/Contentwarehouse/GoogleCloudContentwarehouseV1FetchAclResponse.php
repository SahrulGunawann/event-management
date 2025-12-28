<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1FetchAclResponse extends \Google\Model
{
  protected $metadataType = GoogleCloudContentwarehouseV1ResponseMetadata::class;
  protected $metadataDataType = '';
  protected $policyType = GoogleIamV1Policy::class;
  protected $policyDataType = '';

  
  public function setMetadata(GoogleCloudContentwarehouseV1ResponseMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setPolicy(GoogleIamV1Policy $policy)
  {
    $this->policy = $policy;
  }
  
  public function getPolicy()
  {
    return $this->policy;
  }
}


class_alias(GoogleCloudContentwarehouseV1FetchAclResponse::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1FetchAclResponse');
