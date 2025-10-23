<?php 

                      if(isset($_SESSION['flashSession'])){
                        $data = json_decode($_SESSION['flashSession'] , TRUE);
                    ?>
                      
                      <script>console.log('<?=$data["type"];?>')</script>
                    <?php 
                        if($data['type'] == 'success'){
                    ?>  
                        <script>
                          
                              snackbarText.text("<?=$data['message'];?>");
                                  snackbarIcon.html(success);             
                                  myFunction(); 
                          
                            
                        </script>
                    <?php 
                        unset($_SESSION['flashSession']);
                        }
                        else if($data['type'] == 'error'){
                    ?>
                        <script>
                          
                                snackbarText.text("<?=$data['message'];?>");
                                  snackbarIcon.html(error);             
                                  myFunction(); 
                          
                        </script> 
                    <?php 
                        unset($_SESSION['flashSession']);
                        }
                      }
                      else {
                        // If no session set
                    ?>
                    <?php } ?>
