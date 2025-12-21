<?php


namespace Google\Service\Config;

class TerraformBlueprint extends \Google\Model
{
  
  public $gcsSource;
  protected $gitSourceType = GitSource::class;
  protected $gitSourceDataType = '';
  protected $inputValuesType = TerraformVariable::class;
  protected $inputValuesDataType = 'map';

  
  public function setGcsSource($gcsSource)
  {
    $this->gcsSource = $gcsSource;
  }
  
  public function getGcsSource()
  {
    return $this->gcsSource;
  }
  
  public function setGitSource(GitSource $gitSource)
  {
    $this->gitSource = $gitSource;
  }
  
  public function getGitSource()
  {
    return $this->gitSource;
  }
  
  public function setInputValues($inputValues)
  {
    $this->inputValues = $inputValues;
  }
  
  public function getInputValues()
  {
    return $this->inputValues;
  }
}


class_alias(TerraformBlueprint::class, 'Google_Service_Config_TerraformBlueprint');
