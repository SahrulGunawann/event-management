<?php


namespace Google\Service\ContainerAnalysis;

class Source extends \Google\Collection
{
  protected $collection_key = 'additionalContexts';
  protected $additionalContextsType = SourceContext::class;
  protected $additionalContextsDataType = 'array';
  
  public $artifactStorageSourceUri;
  protected $contextType = SourceContext::class;
  protected $contextDataType = '';
  protected $fileHashesType = FileHashes::class;
  protected $fileHashesDataType = 'map';

  
  public function setAdditionalContexts($additionalContexts)
  {
    $this->additionalContexts = $additionalContexts;
  }
  
  public function getAdditionalContexts()
  {
    return $this->additionalContexts;
  }
  
  public function setArtifactStorageSourceUri($artifactStorageSourceUri)
  {
    $this->artifactStorageSourceUri = $artifactStorageSourceUri;
  }
  
  public function getArtifactStorageSourceUri()
  {
    return $this->artifactStorageSourceUri;
  }
  
  public function setContext(SourceContext $context)
  {
    $this->context = $context;
  }
  
  public function getContext()
  {
    return $this->context;
  }
  
  public function setFileHashes($fileHashes)
  {
    $this->fileHashes = $fileHashes;
  }
  
  public function getFileHashes()
  {
    return $this->fileHashes;
  }
}


class_alias(Source::class, 'Google_Service_ContainerAnalysis_Source');
