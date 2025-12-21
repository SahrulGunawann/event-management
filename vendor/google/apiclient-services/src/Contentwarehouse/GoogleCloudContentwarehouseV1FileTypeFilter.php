<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1FileTypeFilter extends \Google\Model
{
  
  public const FILE_TYPE_FILE_TYPE_UNSPECIFIED = 'FILE_TYPE_UNSPECIFIED';
  
  public const FILE_TYPE_ALL = 'ALL';
  
  public const FILE_TYPE_FOLDER = 'FOLDER';
  
  public const FILE_TYPE_DOCUMENT = 'DOCUMENT';
  
  public const FILE_TYPE_ROOT_FOLDER = 'ROOT_FOLDER';
  
  public $fileType;

  
  public function setFileType($fileType)
  {
    $this->fileType = $fileType;
  }
  
  public function getFileType()
  {
    return $this->fileType;
  }
}


class_alias(GoogleCloudContentwarehouseV1FileTypeFilter::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1FileTypeFilter');
