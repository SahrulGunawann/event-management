<?php


namespace Google\Service\FirebaseDataConnect;

class Source extends \Google\Collection
{
  protected $collection_key = 'files';
  protected $filesType = FirebasedataconnectFile::class;
  protected $filesDataType = 'array';

  
  public function setFiles($files)
  {
    $this->files = $files;
  }
  
  public function getFiles()
  {
    return $this->files;
  }
}


class_alias(Source::class, 'Google_Service_FirebaseDataConnect_Source');
