<?php


namespace Google\Service\ChecksService;

class GoogleChecksRepoScanV1alphaSourceCode extends \Google\Model
{
  
  public $code;
  
  public $endLine;
  
  public $path;
  
  public $startLine;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setEndLine($endLine)
  {
    $this->endLine = $endLine;
  }
  
  public function getEndLine()
  {
    return $this->endLine;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setStartLine($startLine)
  {
    $this->startLine = $startLine;
  }
  
  public function getStartLine()
  {
    return $this->startLine;
  }
}


class_alias(GoogleChecksRepoScanV1alphaSourceCode::class, 'Google_Service_ChecksService_GoogleChecksRepoScanV1alphaSourceCode');
