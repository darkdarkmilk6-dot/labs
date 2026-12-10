window.addEventListener("load", (event) => {
  const submit = document.querySelectorAll("[type=submit1]");

  submit.forEach((item) => {
    item.addEventListener("click", function (event) {
      const confirmed = confirm("Вы уверены, что хотите удалить эту запись?");
      if (!confirmed) {
        event.preventDefault();
        return;
      }
      console.log("Запись удалена");
    });
  });
});
