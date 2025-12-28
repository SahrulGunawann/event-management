<?php


namespace Google\Service\Storagetransfer;

class AwsS3CompatibleData extends \Google\Model
{
  
  public $bucketName;
  
  public $endpoint;
  
  public $path;
  
  public $region;
  protected $s3MetadataType = S3CompatibleMetadata::class;
  protected $s3MetadataDataType = '';

  
  public function setBucketName($bucketName)
  {
    $this->bucketName = $bucketName;
  }
  
  public function getBucketName()
  {
    return $this->bucketName;
  }
  
  public function setEndpoint($endpoint)
  {
    $this->endpoint = $endpoint;
  }
  
  public function getEndpoint()
  {
    return $this->endpoint;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setS3Metadata(S3CompatibleMetadata $s3Metadata)
  {
    $this->s3Metadata = $s3Metadata;
  }
  
  public function getS3Metadata()
  {
    return $this->s3Metadata;
  }
}


class_alias(AwsS3CompatibleData::class, 'Google_Service_Storagetransfer_AwsS3CompatibleData');
