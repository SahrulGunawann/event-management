<?php


namespace Google\Service\Apigateway;

class ApigatewayApiConfigGrpcServiceDefinition extends \Google\Collection
{
  protected $collection_key = 'source';
  protected $fileDescriptorSetType = ApigatewayApiConfigFile::class;
  protected $fileDescriptorSetDataType = '';
  protected $sourceType = ApigatewayApiConfigFile::class;
  protected $sourceDataType = 'array';

  
  public function setFileDescriptorSet(ApigatewayApiConfigFile $fileDescriptorSet)
  {
    $this->fileDescriptorSet = $fileDescriptorSet;
  }
  
  public function getFileDescriptorSet()
  {
    return $this->fileDescriptorSet;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(ApigatewayApiConfigGrpcServiceDefinition::class, 'Google_Service_Apigateway_ApigatewayApiConfigGrpcServiceDefinition');
