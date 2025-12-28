<?php


namespace Google\Service\ChecksService;

class GoogleChecksRepoScanV1alphaCodeAttribution extends \Google\Model
{
  
  public $codeExcerpt;
  
  public $lineNumber;
  
  public $path;
  
  public $startLineNumber;

  
  public function setCodeExcerpt($codeExcerpt)
  {
    $this->codeExcerpt = $codeExcerpt;
  }
  
  public function getCodeExcerpt()
  {
    return $this->codeExcerpt;
  }
  
  public function setLineNumber($lineNumber)
  {
    $this->lineNumber = $lineNumber;
  }
  
  public function getLineNumber()
  {
    return $this->lineNumber;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setStartLineNumber($startLineNumber)
  {
    $this->startLineNumber = $startLineNumber;
  }
  
  public function getStartLineNumber()
  {
    return $this->startLineNumber;
  }
}


class_alias(GoogleChecksRepoScanV1alphaCodeAttribution::class, 'Google_Service_ChecksService_GoogleChecksRepoScanV1alphaCodeAttribution');
