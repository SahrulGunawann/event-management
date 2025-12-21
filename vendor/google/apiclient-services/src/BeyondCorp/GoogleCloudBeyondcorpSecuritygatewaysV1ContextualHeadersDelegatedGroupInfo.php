<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpSecuritygatewaysV1ContextualHeadersDelegatedGroupInfo extends \Google\Model
{
  
  public const OUTPUT_TYPE_OUTPUT_TYPE_UNSPECIFIED = 'OUTPUT_TYPE_UNSPECIFIED';
  
  public const OUTPUT_TYPE_PROTOBUF = 'PROTOBUF';
  
  public const OUTPUT_TYPE_JSON = 'JSON';
  
  public const OUTPUT_TYPE_NONE = 'NONE';
  
  public $outputType;

  
  public function setOutputType($outputType)
  {
    $this->outputType = $outputType;
  }
  
  public function getOutputType()
  {
    return $this->outputType;
  }
}


class_alias(GoogleCloudBeyondcorpSecuritygatewaysV1ContextualHeadersDelegatedGroupInfo::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpSecuritygatewaysV1ContextualHeadersDelegatedGroupInfo');
