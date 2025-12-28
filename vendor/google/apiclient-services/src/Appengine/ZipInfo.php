<?php


namespace Google\Service\Appengine;

class ZipInfo extends \Google\Model
{
  
  public $filesCount;
  
  public $sourceUrl;

  
  public function setFilesCount($filesCount)
  {
    $this->filesCount = $filesCount;
  }
  
  public function getFilesCount()
  {
    return $this->filesCount;
  }
  
  public function setSourceUrl($sourceUrl)
  {
    $this->sourceUrl = $sourceUrl;
  }
  
  public function getSourceUrl()
  {
    return $this->sourceUrl;
  }
}


class_alias(ZipInfo::class, 'Google_Service_Appengine_ZipInfo');
