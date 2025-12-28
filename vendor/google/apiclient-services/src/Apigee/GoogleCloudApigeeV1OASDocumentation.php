<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1OASDocumentation extends \Google\Model
{
  
  public const FORMAT_FORMAT_UNSPECIFIED = 'FORMAT_UNSPECIFIED';
  
  public const FORMAT_YAML = 'YAML';
  
  public const FORMAT_JSON = 'JSON';
  
  public $format;
  protected $specType = GoogleCloudApigeeV1DocumentationFile::class;
  protected $specDataType = '';

  
  public function setFormat($format)
  {
    $this->format = $format;
  }
  
  public function getFormat()
  {
    return $this->format;
  }
  
  public function setSpec(GoogleCloudApigeeV1DocumentationFile $spec)
  {
    $this->spec = $spec;
  }
  
  public function getSpec()
  {
    return $this->spec;
  }
}


class_alias(GoogleCloudApigeeV1OASDocumentation::class, 'Google_Service_Apigee_GoogleCloudApigeeV1OASDocumentation');
