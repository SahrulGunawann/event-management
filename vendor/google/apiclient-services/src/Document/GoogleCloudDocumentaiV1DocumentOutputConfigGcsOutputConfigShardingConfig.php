<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1DocumentOutputConfigGcsOutputConfigShardingConfig extends \Google\Model
{
  
  public $pagesOverlap;
  
  public $pagesPerShard;

  
  public function setPagesOverlap($pagesOverlap)
  {
    $this->pagesOverlap = $pagesOverlap;
  }
  
  public function getPagesOverlap()
  {
    return $this->pagesOverlap;
  }
  
  public function setPagesPerShard($pagesPerShard)
  {
    $this->pagesPerShard = $pagesPerShard;
  }
  
  public function getPagesPerShard()
  {
    return $this->pagesPerShard;
  }
}


class_alias(GoogleCloudDocumentaiV1DocumentOutputConfigGcsOutputConfigShardingConfig::class, 'Google_Service_Document_GoogleCloudDocumentaiV1DocumentOutputConfigGcsOutputConfigShardingConfig');
