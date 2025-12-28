<?php


namespace Google\Service\CloudHealthcare;

class ImportMessagesRequest extends \Google\Model
{
  protected $gcsSourceType = GcsSource::class;
  protected $gcsSourceDataType = '';

  
  public function setGcsSource(GcsSource $gcsSource)
  {
    $this->gcsSource = $gcsSource;
  }
  
  public function getGcsSource()
  {
    return $this->gcsSource;
  }
}


class_alias(ImportMessagesRequest::class, 'Google_Service_CloudHealthcare_ImportMessagesRequest');
