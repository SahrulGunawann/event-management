<?php


namespace Google\Service\Translate;

class InputFile extends \Google\Model
{
  protected $gcsSourceType = GcsInputSource::class;
  protected $gcsSourceDataType = '';
  
  public $usage;

  
  public function setGcsSource(GcsInputSource $gcsSource)
  {
    $this->gcsSource = $gcsSource;
  }
  
  public function getGcsSource()
  {
    return $this->gcsSource;
  }
  
  public function setUsage($usage)
  {
    $this->usage = $usage;
  }
  
  public function getUsage()
  {
    return $this->usage;
  }
}


class_alias(InputFile::class, 'Google_Service_Translate_InputFile');
