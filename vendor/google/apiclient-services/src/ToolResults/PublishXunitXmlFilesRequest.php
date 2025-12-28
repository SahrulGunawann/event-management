<?php


namespace Google\Service\ToolResults;

class PublishXunitXmlFilesRequest extends \Google\Collection
{
  protected $collection_key = 'xunitXmlFiles';
  protected $xunitXmlFilesType = FileReference::class;
  protected $xunitXmlFilesDataType = 'array';

  
  public function setXunitXmlFiles($xunitXmlFiles)
  {
    $this->xunitXmlFiles = $xunitXmlFiles;
  }
  
  public function getXunitXmlFiles()
  {
    return $this->xunitXmlFiles;
  }
}


class_alias(PublishXunitXmlFilesRequest::class, 'Google_Service_ToolResults_PublishXunitXmlFilesRequest');
