<?php


namespace Google\Service\Translate;

class GlossaryInputConfig extends \Google\Model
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


class_alias(GlossaryInputConfig::class, 'Google_Service_Translate_GlossaryInputConfig');
