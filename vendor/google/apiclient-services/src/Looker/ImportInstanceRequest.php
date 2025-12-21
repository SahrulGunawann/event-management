<?php


namespace Google\Service\Looker;

class ImportInstanceRequest extends \Google\Model
{
  
  public $gcsUri;

  
  public function setGcsUri($gcsUri)
  {
    $this->gcsUri = $gcsUri;
  }
  
  public function getGcsUri()
  {
    return $this->gcsUri;
  }
}


class_alias(ImportInstanceRequest::class, 'Google_Service_Looker_ImportInstanceRequest');
