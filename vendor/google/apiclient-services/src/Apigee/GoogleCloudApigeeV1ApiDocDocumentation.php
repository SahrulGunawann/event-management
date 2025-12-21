<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ApiDocDocumentation extends \Google\Model
{
  protected $graphqlDocumentationType = GoogleCloudApigeeV1GraphqlDocumentation::class;
  protected $graphqlDocumentationDataType = '';
  protected $oasDocumentationType = GoogleCloudApigeeV1OASDocumentation::class;
  protected $oasDocumentationDataType = '';

  
  public function setGraphqlDocumentation(GoogleCloudApigeeV1GraphqlDocumentation $graphqlDocumentation)
  {
    $this->graphqlDocumentation = $graphqlDocumentation;
  }
  
  public function getGraphqlDocumentation()
  {
    return $this->graphqlDocumentation;
  }
  
  public function setOasDocumentation(GoogleCloudApigeeV1OASDocumentation $oasDocumentation)
  {
    $this->oasDocumentation = $oasDocumentation;
  }
  
  public function getOasDocumentation()
  {
    return $this->oasDocumentation;
  }
}


class_alias(GoogleCloudApigeeV1ApiDocDocumentation::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ApiDocDocumentation');
