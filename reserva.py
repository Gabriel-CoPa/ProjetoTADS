from flask import Flask, request, render_template, redirect, url_for
import mysql.connector

app = Flask(__name__)

# Página inicial
@app.route('/')
def index():
    return render_template('index.html')  

# Negócio para receber reservas
@app.route('/reserva', methods=['POST'])
def reserva():
    try:
        # isso aq pega dados do formulário
        nome = request.form['nome']
        email = request.form['email']

        # isso conecta ao banco de dados (pessoal do outro grupo, é aq q vcs vão substituir)
        conn = mysql.connector.connect(
            host="",      # host do banco
            user="",    # usuário do banco
            password="",  # senha
            database=""   # nome do banco
        )
        cursor = conn.cursor()
        cursor.execute(
            "INSERT INTO reservas (nome, email) VALUES (%s, %s)",
            (nome, email)
        )
        conn.commit()
        cursor.close()
        conn.close()

        # Volta em caso de sucesso
        return "Reserva realizada com sucesso!"
    except Exception as e:
        # Volta em caso de erro
        return f"Ocorreu um erro: {e}"

if __name__ == '__main__':
    app.run(debug=True)
