const listCountries = document.querySelectorAll('#list-countries > ul > li');

const objectListCountries = {
  "Estados Unidos": "US",
  "Perú": "PE",
  "Argentina": "AR",
  "Ecuador": "EC",
  "Brasil": "BR",
  "Chile": "CL",
  "Panamá": "PA",
  "Costa Rica": "CR",
  "Uruguay": "UY",
  "Paraguay": "PY",
  "Colombia": "CO",
  "Bolivia": "BO",
  "México": "MX",
  "Canadá": "CA",
  "El Salvador": "SV",
  "Guatemala": "GT",
  "Honduras": "HN",
  "Nicaragua": "NI",
  "República Dominicana": "DO",
  "Rusia": "RU",
  "Alemania": "DE",
  "Bélgica": "BE",
  "España": "ES",
  "Francia": "FR",
  "Italia": "IT",
  "Países Bajos": "NL",
  "Portugal": "PT",
  "República de Irlanda": "IE",
  "Reino Unido": "GB"
};

listCountries.forEach((el) => {
	
    el.addEventListener('mouseover', function() {
        const content = this.textContent;
        const country = content.slice(2, content.length - 1);
        const countryCode = objectListCountries[country];
        const countrySVG = document.getElementById(countryCode);
        
        countrySVG.classList.add('selected');
        this.classList.add('selected');
    });
    
    el.addEventListener('mouseleave', function() {
        const content = this.textContent;
        const country = content.slice(2, content.length - 1);
        const countryCode = objectListCountries[country];
        const countrySVG = document.getElementById(countryCode);
		
        countrySVG.classList.remove('selected');
        this.classList.remove('selected');
    });
});