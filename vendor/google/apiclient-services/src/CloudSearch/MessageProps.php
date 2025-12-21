<?php


namespace Google\Service\CloudSearch;

class MessageProps extends \Google\Model
{
  protected $babelPropsType = BabelMessageProps::class;
  protected $babelPropsDataType = '';

  
  public function setBabelProps(BabelMessageProps $babelProps)
  {
    $this->babelProps = $babelProps;
  }
  
  public function getBabelProps()
  {
    return $this->babelProps;
  }
}


class_alias(MessageProps::class, 'Google_Service_CloudSearch_MessageProps');
