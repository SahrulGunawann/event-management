<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteMessageProps extends \Google\Model
{
  protected $babelPropsType = AppsDynamiteBabelMessageProps::class;
  protected $babelPropsDataType = '';

  
  public function setBabelProps(AppsDynamiteBabelMessageProps $babelProps)
  {
    $this->babelProps = $babelProps;
  }
  
  public function getBabelProps()
  {
    return $this->babelProps;
  }
}


class_alias(AppsDynamiteMessageProps::class, 'Google_Service_CloudSearch_AppsDynamiteMessageProps');
