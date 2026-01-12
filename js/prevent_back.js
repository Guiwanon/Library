function prevent_back(){
    window.history.forward()
};
setTimeout("prevent_back()",0);
    window.onunload=function(){null;}